import {Table} from "./Table.jsx";
import {useState} from "react";
import {EditPixel} from "./EditPixel.jsx";
import {FacebookPixelCreate} from "./FacebookPixelCreate.jsx";
import styled from "styled-components";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``

export function FacebookIndexPage({data, csrfToken}) {

    const [pixels, setPixels] = useState(data.pixel);
    const [editingPixel, setEditingPixel] = useState(null);
    const [showEditModal, setShowEditModal] = useState(false);
    const [showCreateModal, setShowCreateModal] = useState(false);

    const deletePixel = (pixelId) => {
        fetch('/integration/facebook/' + pixelId, {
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
                if (data.status === 'ok') deletePixelFromCollection(pixelId);
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const editPixel = (pixelId) => {
        let pixel = null;

        data.pixel.map(function (item) {
            if (item.id === pixelId) pixel = item;
        });

        setEditingPixel(pixel);
        setShowEditModal(true);
    };

    const copyPixel = (pixelId) => {
        fetch('/integration/facebook/copy', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                'pixel': pixelId,
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') window.location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const updatePixel = (id, name, pixelId, token, keitaroDomain, keitaroToken, sub1, sub2, sub3) => {
        fetch('/integration/facebook/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'pixelId': pixelId,
                'pixelToken': token,
                'keitaroDomain': keitaroDomain,
                'keitaroAccessToken': keitaroToken,
                'sub1': sub1,
                'sub2': sub2,
                'sub3': sub3,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const deletePixelFromCollection = (pixelId) => {
        data.pixel = data.pixel.filter(function (item) {
            return item.id !== pixelId;
        });

        setPixels(data.pixel)
        setShowEditModal(false);
    };

    const closeEditForm = () => {
        setShowEditModal(false);
    }

    const closeCreateForm = () => {
        setShowCreateModal(false);
    }

    const createPixel = (name, pixelId, token, keitaroDomain, keitaroToken, sub1, sub2, sub3) => {
        fetch('/integration/facebook', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'pixelId': pixelId,
                'pixelToken': token,
                'keitaroDomain': keitaroDomain,
                'keitaroAccessToken': keitaroToken,
                'sub1': sub1,
                'sub2': sub2,
                'sub3': sub3,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    return <>
        <Table pixels={pixels} deletePixel={deletePixel} editPixel={editPixel} copyPixel={copyPixel} />
        { showEditModal && <EditPixel showForm={showEditModal} closeForm={closeEditForm} updatePixel={updatePixel}
                   pixel={editingPixel}/>
        }
        <FacebookPixelCreate showForm={showCreateModal}
                   handleClose={closeCreateForm}
                   createPixel={createPixel} />

        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>Добавить пиксель</button>
        </FooterButtonBlock>
    </>;
}