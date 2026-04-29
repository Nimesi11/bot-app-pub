import {useEffect, useState} from "react";
import styled from "styled-components";

import {BotTable} from "./BotTable.jsx";
import {BotCreate} from "./BotCreate.jsx";
import {BotIndexFilter} from "./BotIndexFilter.jsx";
import {ModalConfirmationDelete} from "../../Components/ModalConfirmationDelete.jsx";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})`
`

export function BotIndexPage({data, csrfToken}) {
    const [bots, setBots] = useState(data.bots);
    const [filterProject, setFilterProject] = useState(-1)
    const [filterSearch, setFilterSearch] = useState('')
    const [showModal, SetShowModal] = useState(false);
    const [showDeleteModal, setShowDeleteModal] = useState(false);
    const [deleteBotId, setDeleteBotId] = useState(-1);

    const removeDeletedBotFromListBots = (deletedBotId) => {
        data.bots = data.bots.filter(function (item) {
            return item.id !== deletedBotId;
        });

        setBots(data.bots)
    };

    const requestDeleteBot = (botId) => {
        setShowDeleteModal(true);
        setDeleteBotId(botId);
    };

    const requestArchiveBot = (botId) => {
        fetch('/bot/' + botId + '/archive', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') {
                    removeDeletedBotFromListBots(botId);
                }
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const copyBot = (botId) => {
        fetch('/bot/' + botId + '/copy', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                window.location.reload()
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    const createBot = (name, token, telegramLink, enable, timeZone, project) => {
        fetch('/bot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'token': token,
                'timeZone': timeZone,
                'enable': Boolean(enable),
                'link': telegramLink,
                'project': project,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') {
                    handleCloseCreateModal();
                    window.location.reload();
                }
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const handleCloseCreateModal = () => SetShowModal(false);

    const filterBots = () => {
        let filterBots = data.bots;

        if (filterProject !== -1) {
            filterBots = filterBots.filter(function (item) {
                return parseInt(item.projectId, 10) === filterProject;
            });
        }

        if (filterSearch !== '') {
            filterBots = filterBots.filter(function (item) {
                return item.name.toLowerCase().includes(filterSearch.toLowerCase());
            });
        }

        setBots(filterBots);
    };

    const confirmedDeleteBot = () => {
        closeDeleteModal();
        fetch('/bot/' + deleteBotId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') removeDeletedBotFromListBots(deleteBotId);
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    const closeDeleteModal = () => setShowDeleteModal(false);

    useEffect(() => {
        filterBots();
    }, [filterSearch, filterProject])

    return <>
        <BotIndexFilter projects={data.projects} setFilterSearch={setFilterSearch} setFilterProject={setFilterProject} />
        <BotTable bots={bots} deleteBot={requestDeleteBot} copyBot={copyBot} archiveBot={requestArchiveBot} />
        <BotCreate showForm={showModal}
                   handleClose={handleCloseCreateModal}
                   timeZones={data.timeZones}
                   projects={data.projects}
                   createBot={createBot} />
        <ModalConfirmationDelete
            showModal={showDeleteModal}
            closeModal={closeDeleteModal}
            confirmationDelete={confirmedDeleteBot}
        />
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => SetShowModal(true)}>Добавить бота</button>
        </FooterButtonBlock>
        <br/><br/>
    </>;
}