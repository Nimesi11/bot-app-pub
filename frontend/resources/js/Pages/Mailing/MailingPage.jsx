import {useEffect, useState} from "react";


import {Filter} from './Filter.jsx';
import {MailingTable} from './MailingTable.jsx';
import styled from "styled-components";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})`
`

export function MailingPage({data, csrfToken}) {
    const [filterBot, setFilterBot] = useState(-1);
    const [filterTag, setFilterTag] = useState(-1);
    const [filterSearch, setFilterSearch] = useState('');
    const [mailings, setMailings] = useState(data.mailings);

    const filters = {
        bots: data.filters.bots,
        tags: data.filters.tags,
    };

    const filterMailings = () => {
        let filterMailings = data.mailings;

        if (filterBot !== -1) {
            filterMailings = filterMailings.filter(function (item) {
                return item.bot === filterBot;
            });
        }

        if (filterTag !== -1) {
            filterMailings = filterMailings.filter(function (item) {
                return item.filters.tag === filterTag;
            });
        }

        if (filterSearch !== '') {
            filterMailings = filterMailings.filter(function (item) {
                return item.filters.botName.toLowerCase().includes(filterSearch.toLowerCase());
            });
        }

        setMailings(filterMailings);
    };

    const removeMailingFromList = (dropMailingId) => {
        data.mailings = data.mailings.filter(function (item) {
            return item.id !== dropMailingId;
        });
        filterMailings();
    };

    const deleteMailing = (mailingId) => {
        fetch('/mailing/' + mailingId, {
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
                if (data.status === 'ok') removeMailingFromList(mailingId);
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    useEffect(() => {
        filterMailings();
    }, [filterSearch, filterBot, filterTag])

    return <>
        <Filter filters={filters} setFilterSearch={setFilterSearch} setFilterBot={setFilterBot} setFilterTag={setFilterTag}/>
        <MailingTable mailings={mailings} deleteMailing={deleteMailing}/>
        <FooterButtonBlock>
            <a className="btn btn-info btn-sm" href="/mailing/create">Добавить рассылку</a>
        </FooterButtonBlock>
        <br/><br/>
    </>;
}